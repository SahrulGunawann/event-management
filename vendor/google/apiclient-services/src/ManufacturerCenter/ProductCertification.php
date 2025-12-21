<?php


namespace Google\Service\ManufacturerCenter;

class ProductCertification extends \Google\Collection
{
  protected $collection_key = 'productType';
  
  public $brand;
  protected $certificationType = Certification::class;
  protected $certificationDataType = 'array';
  
  public $countryCode;
  protected $destinationStatusesType = DestinationStatus::class;
  protected $destinationStatusesDataType = 'array';
  protected $issuesType = Issue::class;
  protected $issuesDataType = 'array';
  
  public $mpn;
  
  public $name;
  
  public $productCode;
  
  public $productType;
  
  public $title;

  
  public function setBrand($brand)
  {
    $this->brand = $brand;
  }
  
  public function getBrand()
  {
    return $this->brand;
  }
  
  public function setCertification($certification)
  {
    $this->certification = $certification;
  }
  
  public function getCertification()
  {
    return $this->certification;
  }
  
  public function setCountryCode($countryCode)
  {
    $this->countryCode = $countryCode;
  }
  
  public function getCountryCode()
  {
    return $this->countryCode;
  }
  
  public function setDestinationStatuses($destinationStatuses)
  {
    $this->destinationStatuses = $destinationStatuses;
  }
  
  public function getDestinationStatuses()
  {
    return $this->destinationStatuses;
  }
  
  public function setIssues($issues)
  {
    $this->issues = $issues;
  }
  
  public function getIssues()
  {
    return $this->issues;
  }
  
  public function setMpn($mpn)
  {
    $this->mpn = $mpn;
  }
  
  public function getMpn()
  {
    return $this->mpn;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setProductCode($productCode)
  {
    $this->productCode = $productCode;
  }
  
  public function getProductCode()
  {
    return $this->productCode;
  }
  
  public function setProductType($productType)
  {
    $this->productType = $productType;
  }
  
  public function getProductType()
  {
    return $this->productType;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(ProductCertification::class, 'Google_Service_ManufacturerCenter_ProductCertification');
