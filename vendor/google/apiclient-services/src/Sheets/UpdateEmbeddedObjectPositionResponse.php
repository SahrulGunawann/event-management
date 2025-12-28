<?php


namespace Google\Service\Sheets;

class UpdateEmbeddedObjectPositionResponse extends \Google\Model
{
  protected $positionType = EmbeddedObjectPosition::class;
  protected $positionDataType = '';

  
  public function setPosition(EmbeddedObjectPosition $position)
  {
    $this->position = $position;
  }
  
  public function getPosition()
  {
    return $this->position;
  }
}


class_alias(UpdateEmbeddedObjectPositionResponse::class, 'Google_Service_Sheets_UpdateEmbeddedObjectPositionResponse');
