<?php


namespace Google\Service\CloudSearch;

class StoredParticipantId extends \Google\Model
{
  
  public $gaiaId;

  
  public function setGaiaId($gaiaId)
  {
    $this->gaiaId = $gaiaId;
  }
  
  public function getGaiaId()
  {
    return $this->gaiaId;
  }
}


class_alias(StoredParticipantId::class, 'Google_Service_CloudSearch_StoredParticipantId');
