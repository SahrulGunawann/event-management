<?php


namespace Google\Service\OnDemandScanning;

class FileLocation extends \Google\Model
{
  
  public $filePath;
  protected $layerDetailsType = LayerDetails::class;
  protected $layerDetailsDataType = '';

  
  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;
  }
  
  public function getFilePath()
  {
    return $this->filePath;
  }
  
  public function setLayerDetails(LayerDetails $layerDetails)
  {
    $this->layerDetails = $layerDetails;
  }
  
  public function getLayerDetails()
  {
    return $this->layerDetails;
  }
}


class_alias(FileLocation::class, 'Google_Service_OnDemandScanning_FileLocation');
