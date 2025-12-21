<?php


namespace Google\Service\Walletobjects;

class LoyaltyPoints extends \Google\Model
{
  protected $balanceType = LoyaltyPointsBalance::class;
  protected $balanceDataType = '';
  
  public $label;
  protected $localizedLabelType = LocalizedString::class;
  protected $localizedLabelDataType = '';

  
  public function setBalance(LoyaltyPointsBalance $balance)
  {
    $this->balance = $balance;
  }
  
  public function getBalance()
  {
    return $this->balance;
  }
  
  public function setLabel($label)
  {
    $this->label = $label;
  }
  
  public function getLabel()
  {
    return $this->label;
  }
  
  public function setLocalizedLabel(LocalizedString $localizedLabel)
  {
    $this->localizedLabel = $localizedLabel;
  }
  
  public function getLocalizedLabel()
  {
    return $this->localizedLabel;
  }
}


class_alias(LoyaltyPoints::class, 'Google_Service_Walletobjects_LoyaltyPoints');
