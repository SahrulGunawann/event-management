<?php


namespace Google\Service\AndroidPublisher;

class ConvertRegionPricesResponse extends \Google\Model
{
  protected $convertedOtherRegionsPriceType = ConvertedOtherRegionsPrice::class;
  protected $convertedOtherRegionsPriceDataType = '';
  protected $convertedRegionPricesType = ConvertedRegionPrice::class;
  protected $convertedRegionPricesDataType = 'map';
  protected $regionVersionType = RegionsVersion::class;
  protected $regionVersionDataType = '';

  
  public function setConvertedOtherRegionsPrice(ConvertedOtherRegionsPrice $convertedOtherRegionsPrice)
  {
    $this->convertedOtherRegionsPrice = $convertedOtherRegionsPrice;
  }
  
  public function getConvertedOtherRegionsPrice()
  {
    return $this->convertedOtherRegionsPrice;
  }
  
  public function setConvertedRegionPrices($convertedRegionPrices)
  {
    $this->convertedRegionPrices = $convertedRegionPrices;
  }
  
  public function getConvertedRegionPrices()
  {
    return $this->convertedRegionPrices;
  }
  
  public function setRegionVersion(RegionsVersion $regionVersion)
  {
    $this->regionVersion = $regionVersion;
  }
  
  public function getRegionVersion()
  {
    return $this->regionVersion;
  }
}


class_alias(ConvertRegionPricesResponse::class, 'Google_Service_AndroidPublisher_ConvertRegionPricesResponse');
