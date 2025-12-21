<?php


namespace Google\Service\OnDemandScanning;

class GrafeasV1FileLocation extends \Google\Model
{
  
  public $filePath;
  protected $layerDetailsType = GrafeasV1LayerDetails::class;
  protected $layerDetailsDataType = '';

  
  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;
  }
  
  public function getFilePath()
  {
    return $this->filePath;
  }
  
  public function setLayerDetails(GrafeasV1LayerDetails $layerDetails)
  {
    $this->layerDetails = $layerDetails;
  }
  
  public function getLayerDetails()
  {
    return $this->layerDetails;
  }
}


class_alias(GrafeasV1FileLocation::class, 'Google_Service_OnDemandScanning_GrafeasV1FileLocation');
