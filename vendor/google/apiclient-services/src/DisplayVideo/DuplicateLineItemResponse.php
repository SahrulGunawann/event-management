<?php


namespace Google\Service\DisplayVideo;

class DuplicateLineItemResponse extends \Google\Model
{
  
  public $duplicateLineItemId;

  
  public function setDuplicateLineItemId($duplicateLineItemId)
  {
    $this->duplicateLineItemId = $duplicateLineItemId;
  }
  
  public function getDuplicateLineItemId()
  {
    return $this->duplicateLineItemId;
  }
}


class_alias(DuplicateLineItemResponse::class, 'Google_Service_DisplayVideo_DuplicateLineItemResponse');
