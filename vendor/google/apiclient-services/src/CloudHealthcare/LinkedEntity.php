<?php


namespace Google\Service\CloudHealthcare;

class LinkedEntity extends \Google\Model
{
  
  public $entityId;

  
  public function setEntityId($entityId)
  {
    $this->entityId = $entityId;
  }
  
  public function getEntityId()
  {
    return $this->entityId;
  }
}


class_alias(LinkedEntity::class, 'Google_Service_CloudHealthcare_LinkedEntity');
