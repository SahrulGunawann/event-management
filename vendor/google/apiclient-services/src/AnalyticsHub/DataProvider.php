<?php


namespace Google\Service\AnalyticsHub;

class DataProvider extends \Google\Model
{
  
  public $name;
  
  public $primaryContact;

  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setPrimaryContact($primaryContact)
  {
    $this->primaryContact = $primaryContact;
  }
  
  public function getPrimaryContact()
  {
    return $this->primaryContact;
  }
}


class_alias(DataProvider::class, 'Google_Service_AnalyticsHub_DataProvider');
