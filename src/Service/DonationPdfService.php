<?php

namespace App\Service;

use App\Entity\Donation;
use App\Enum\DonationType;
use Dompdf\Dompdf;
use Dompdf\Options;
use Twig\Environment;

class DonationPdfService
{
    public function __construct(
        private readonly Environment $twig
    ) {
    }

    /**
     * Generate PDF content from a donation
     * 
     * @return string The PDF content as binary string
     */
    public function generatePdf(Donation $donation): string
    {
        $html = $this->renderHtml($donation);
        
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');
        
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();
        
        return $dompdf->output();
    }

    /**
     * Render HTML for the donation PDF
     */
    public function renderHtml(Donation $donation): string
    {
        return $this->twig->render('Authentification/donation/pdf.html.twig', [
            'donation' => $donation,
            'donationDetails' => $this->getDonationDetails($donation),
        ]);
    }

    /**
     * Get formatted filename for the PDF
     */
    public function getFilename(Donation $donation): string
    {
        $donationType = $donation->getDonationType();
        $type = $donationType !== null ? strtolower($donationType->value) : 'donation';
        $donationDate = $donation->getDonationDate();
        $date = $donationDate !== null ? $donationDate->format('Y-m-d') : date('Y-m-d');
        
        return sprintf('donation-%s-%s-%d.pdf', $type, $date, $donation->getId() ?? 0);
    }

    /**
     * Get structured donation details based on type
     * 
     * @return array<string, mixed>
     */
    public function getDonationDetails(Donation $donation): array
    {
        $details = [
            'type' => $donation->getDonationType()?->value,
            'status' => $donation->getTransactionStatus()?->value,
            'date' => $donation->getDonationDate()?->format('F j, Y'),
        ];

        switch ($donation->getDonationType()) {
            case DonationType::MONEY:
                $details['amount'] = $donation->getAmount();
                $details['formattedAmount'] = '$' . number_format((float) $donation->getAmount(), 2);
                break;
                
            case DonationType::GOODS:
                $details['goodsType'] = $donation->getGoodsType();
                $details['goodsDescription'] = $donation->getGoodsDescription();
                $details['goodsQuantity'] = $donation->getGoodsQuantity();
                $details['goodsCondition'] = $donation->getGoodsCondition();
                $details['estimatedValue'] = $donation->getEstimatedValue();
                $details['formattedEstimatedValue'] = $donation->getEstimatedValue() 
                    ? '$' . number_format((float) $donation->getEstimatedValue(), 2) 
                    : null;
                break;
                
            case DonationType::SERVICES:
                $details['serviceType'] = $donation->getServiceType();
                $details['serviceDescription'] = $donation->getServiceDescription();
                $details['estimatedHours'] = $donation->getEstimatedHours();
                $details['skills'] = $donation->getSkills();
                $details['availabilityDate'] = $donation->getAvailabilityDate()?->format('F j, Y');
                break;
        }

        // Add donor info
        $user = $donation->getUser();
        if ($user) {
            $details['donorName'] = trim(($user->getFirstName() ?? '') . ' ' . ($user->getLastName() ?? '')) ?: 'Anonymous';
            $details['donorEmail'] = $user->getEmail() ?? '';
        }

        return $details;
    }
}
