<?php
declare(strict_types=1);

/**
 * Appan Pharmacy Management System - VAT Configuration
 * Configurable VAT rates for Nepalese regulatory compliance.
 * 
 * @package AppanPharmacy
 */

namespace AppanPharmacy\Localization;

/**
 * VAT Configuration class
 */
class VatConfig
{
    /** @var float Standard VAT rate (13% for Nepal) */
    protected float $standardRate = 0.13;

    /** @var float[] Reduced VAT rates by category */
    protected array $reducedRates = [];

    /** @var bool Whether prices include VAT by default */
    protected bool $pricesIncludeVat = false;

    /**
     * Get standard VAT rate
     * 
     * @return float
     */
    public function standardRate(): float
    {
        return $this->standardRate;
    }

    /**
     * Set standard VAT rate
     * 
     * @param float $rate
     * @return $this
     */
    public function setStandardRate(float $rate): self
    {
        $this->standardRate = $rate;
        return $this;
    }

    /**
     * Get reduced VAT rate for a category
     * 
     * @param string $category
     * @return float|null
     */
    public function reducedRate(?string $category): ?float
    {
        return $this->reducedRates[$category] ?? null;
    }

    /**
     * Set reduced VAT rate for a category
     * 
     * @param string $category
     * @param float $rate
     * @return $this
     */
    public function setReducedRate(string $category, float $rate): self
    {
        $this->reducedRates[$category] = $rate;
        return $this;
    }

    /**
     * Check if prices include VAT
     * 
     * @return bool
     */
    public function pricesIncludeVat(): bool
    {
        return $this->pricesIncludeVat;
    }

    /**
     * Set whether prices include VAT
     * 
     * @param bool $include
     * @return $this
     */
    public function setPricesIncludeVat(bool $include): self
    {
        $this->pricesIncludeVat = $include;
        return $this;
    }

    /**
     * Calculate VAT on an amount
     * 
     * @param float $amount Base amount
     * @return float VAT amount
     */
    public function calculateVat(float $amount): float
    {
        return round($amount * $this->standardRate, 2);
    }

    /**
     * Calculate total with VAT
     * 
     * @param float $amount Base amount
     * @return float Total amount including VAT
     */
    public function totalWithVat(float $amount): float
    {
        return round($amount + $this->calculateVat($amount), 2);
    }

    /**
     * Calculate base amount from total with VAT
     * 
     * @param float $total Total amount including VAT
     * @return float Base amount
     */
    public function baseFromTotal(float $total): float
    {
        return round($total / (1 + $this->standardRate), 2);
    }

    /**
     * Get all configured VAT rates
     * 
     * @return array
     */
    public function allRates(): array
    {
        return [
            'standard' => $this->standardRate,
            'reduced' => $this->reducedRates,
            'prices_include_vat' => $this->pricesIncludeVat,
        ];
    }
}
