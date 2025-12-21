<?php


namespace Google\Service\Slides;

class RefreshSheetsChartRequest extends \Google\Model
{
  
  public $objectId;

  
  public function setObjectId($objectId)
  {
    $this->objectId = $objectId;
  }
  
  public function getObjectId()
  {
    return $this->objectId;
  }
}


class_alias(RefreshSheetsChartRequest::class, 'Google_Service_Slides_RefreshSheetsChartRequest');
