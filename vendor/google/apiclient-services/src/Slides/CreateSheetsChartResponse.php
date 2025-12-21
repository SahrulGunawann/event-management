<?php


namespace Google\Service\Slides;

class CreateSheetsChartResponse extends \Google\Model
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


class_alias(CreateSheetsChartResponse::class, 'Google_Service_Slides_CreateSheetsChartResponse');
