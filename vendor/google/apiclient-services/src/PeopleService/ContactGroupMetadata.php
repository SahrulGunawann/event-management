<?php


namespace Google\Service\PeopleService;

class ContactGroupMetadata extends \Google\Model
{
  
  public $deleted;
  
  public $updateTime;

  
  public function setDeleted($deleted)
  {
    $this->deleted = $deleted;
  }
  
  public function getDeleted()
  {
    return $this->deleted;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(ContactGroupMetadata::class, 'Google_Service_PeopleService_ContactGroupMetadata');
