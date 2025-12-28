<?php


namespace Google\Service\AuthorizedBuyersMarketplace;

class UpdateDealRequest extends \Google\Model
{
  protected $dealType = Deal::class;
  protected $dealDataType = '';
  
  public $updateMask;

  
  public function setDeal(Deal $deal)
  {
    $this->deal = $deal;
  }
  
  public function getDeal()
  {
    return $this->deal;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(UpdateDealRequest::class, 'Google_Service_AuthorizedBuyersMarketplace_UpdateDealRequest');
