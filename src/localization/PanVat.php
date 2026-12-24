<?php
declare(strict_types=1);

/**
 * Appan Pharmacy Management System - PAN/VAT Registration
 * PAN (Permanent Account Number) and VAT (Value Added Tax) registration fields.
 * 
 * @package AppanPharmacy
 */

namespace AppanPharmacy\Localization;

/**
 * PAN/VAT registration class
 */
class PanVat
{
    /** @var string PAN (Permanent Account Number) */
    protected string $pan = '';

    /** @var string VAT (Value Added Tax) number */
    protected string $vat = '';

    /**
     * Set PAN number
     * 
     * @param string $pan
     * @return $this
     */
    public function setPan(string $pan): self
    {
        $this->pan = $pan;
        return $this;
    }

    /**
     * Get PAN number
     * 
     * @return string
     */
    public function getPan(): string
    {
        return $this->pan;
    }

    /**
     * Set VAT number
     * 
     * @param string $vat
     * @return $this
     */
    public function setVat(string $vat): self
    {
        $this->vat = $vat;
        return $this;
    }

    /**
     * Get VAT number
     * 
     * @return string
     */
    public function getVat(): string
    {
        return $this->vat;
    }

    /**
     * Validate PAN format (Nepal format: 5 letters + 4 digits + 1 letter)
     * 
     * @param string $pan
     * @return bool
     */
    public function validatePan(string $pan): bool
    {
        return preg_match('/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/i', $pan) ? true : false;
    }

    /**
     * Validate VAT format (Nepal VAT: 13 digits)
     * 
     * @param string $vat
     * @return bool
     */
    public function validateVat(string $vat): bool
    {
        return preg_match('/^[0-9]{13}$/', $vat) ? true : false;
    }

    /**
     * Get full registration details
     * 
     * @return array
     */
    public function details(): array
    {
        return [
            'pan' => $this->pan,
            'vat' => $this->vat,
            'pan_valid' => $this->validatePan($this->pan),
            'vat_valid' => $this->validateVat($this->vat),
        ];
    }
}
