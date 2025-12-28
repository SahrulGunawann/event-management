<?php


namespace Google\Service\ShoppingContent;

class PosDataProvidersPosDataProvider extends \Google\Model
{
  
  public $displayName;
  
  public $fullName;
  
  public $providerId;

  
  public function setDisplayName($displayName)
  {
    $this->displayName = $displayName;
  }
  
  public function getDisplayName()
  {
    return $this->displayName;
  }
  
  public function setFullName($fullName)
  {
    $this->fullName = $fullName;
  }
  
  public function getFullName()
  {
    return $this->fullName;
  }
  
  public function setProviderId($providerId)
  {
    $this->providerId = $providerId;
  }
  
  public function getProviderId()
  {
    return $this->providerId;
  }
}


class_alias(PosDataProvidersPosDataProvider::class, 'Google_Service_ShoppingContent_PosDataProvidersPosDataProvider');
