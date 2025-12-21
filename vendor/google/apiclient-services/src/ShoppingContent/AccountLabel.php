<?php


namespace Google\Service\ShoppingContent;

class AccountLabel extends \Google\Model
{
  
  public const LABEL_TYPE_LABEL_TYPE_UNSPECIFIED = 'LABEL_TYPE_UNSPECIFIED';
  
  public const LABEL_TYPE_MANUAL = 'MANUAL';
  
  public const LABEL_TYPE_AUTOMATIC = 'AUTOMATIC';
  
  public $accountId;
  
  public $description;
  
  public $labelId;
  
  public $labelType;
  
  public $name;

  
  public function setAccountId($accountId)
  {
    $this->accountId = $accountId;
  }
  
  public function getAccountId()
  {
    return $this->accountId;
  }
  
  public function setDescription($description)
  {
    $this->description = $description;
  }
  
  public function getDescription()
  {
    return $this->description;
  }
  
  public function setLabelId($labelId)
  {
    $this->labelId = $labelId;
  }
  
  public function getLabelId()
  {
    return $this->labelId;
  }
  
  public function setLabelType($labelType)
  {
    $this->labelType = $labelType;
  }
  
  public function getLabelType()
  {
    return $this->labelType;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
}


class_alias(AccountLabel::class, 'Google_Service_ShoppingContent_AccountLabel');
