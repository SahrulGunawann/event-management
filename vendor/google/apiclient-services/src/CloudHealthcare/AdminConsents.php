<?php


namespace Google\Service\CloudHealthcare;

class AdminConsents extends \Google\Collection
{
  protected $collection_key = 'names';
  
  public $names;

  
  public function setNames($names)
  {
    $this->names = $names;
  }
  
  public function getNames()
  {
    return $this->names;
  }
}


class_alias(AdminConsents::class, 'Google_Service_CloudHealthcare_AdminConsents');
