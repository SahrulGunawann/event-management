<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2PinControlMetadata extends \Google\Model
{
  protected $allMatchedPinsType = GoogleCloudRetailV2PinControlMetadataProductPins::class;
  protected $allMatchedPinsDataType = 'map';
  protected $droppedPinsType = GoogleCloudRetailV2PinControlMetadataProductPins::class;
  protected $droppedPinsDataType = 'map';

  
  public function setAllMatchedPins($allMatchedPins)
  {
    $this->allMatchedPins = $allMatchedPins;
  }
  
  public function getAllMatchedPins()
  {
    return $this->allMatchedPins;
  }
  
  public function setDroppedPins($droppedPins)
  {
    $this->droppedPins = $droppedPins;
  }
  
  public function getDroppedPins()
  {
    return $this->droppedPins;
  }
}


class_alias(GoogleCloudRetailV2PinControlMetadata::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2PinControlMetadata');
