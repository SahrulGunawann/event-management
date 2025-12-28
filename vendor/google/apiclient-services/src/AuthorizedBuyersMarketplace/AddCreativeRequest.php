<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class AddCreativeRequest extends \Google\Model
{
  
  public $creative;

  
  public function setCreative($creative)
  {
    $this->creative = $creative;
  }
  
  public function getCreative()
  {
    return $this->creative;
  }
}


class_alias(AddCreativeRequest::class, 'Google_Service_AuthorizedBuyersMarketplace_AddCreativeRequest');
