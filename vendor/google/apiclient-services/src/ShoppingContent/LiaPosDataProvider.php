<?php


namespace Google\Service\ShoppingContent;

class LiaPosDataProvider extends \Google\Model
{
  
  public $posDataProviderId;
  
  public $posExternalAccountId;

  
  public function setPosDataProviderId($posDataProviderId)
  {
    $this->posDataProviderId = $posDataProviderId;
  }
  
  public function getPosDataProviderId()
  {
    return $this->posDataProviderId;
  }
  
  public function setPosExternalAccountId($posExternalAccountId)
  {
    $this->posExternalAccountId = $posExternalAccountId;
  }
  
  public function getPosExternalAccountId()
  {
    return $this->posExternalAccountId;
  }
}


class_alias(LiaPosDataProvider::class, 'Google_Service_ShoppingContent_LiaPosDataProvider');
