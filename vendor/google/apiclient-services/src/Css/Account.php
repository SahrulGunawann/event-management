<?php


namespace Google\Service\Css;

class Account extends \Google\Collection
{
  
  public const ACCOUNT_TYPE_ACCOUNT_TYPE_UNSPECIFIED = 'ACCOUNT_TYPE_UNSPECIFIED';
  
  public const ACCOUNT_TYPE_CSS_GROUP = 'CSS_GROUP';
  
  public const ACCOUNT_TYPE_CSS_DOMAIN = 'CSS_DOMAIN';
  
  public const ACCOUNT_TYPE_MC_PRIMARY_CSS_MCA = 'MC_PRIMARY_CSS_MCA';
  
  public const ACCOUNT_TYPE_MC_CSS_MCA = 'MC_CSS_MCA';
  
  public const ACCOUNT_TYPE_MC_MARKETPLACE_MCA = 'MC_MARKETPLACE_MCA';
  
  public const ACCOUNT_TYPE_MC_OTHER_MCA = 'MC_OTHER_MCA';
  
  public const ACCOUNT_TYPE_MC_STANDALONE = 'MC_STANDALONE';
  
  public const ACCOUNT_TYPE_MC_MCA_SUBACCOUNT = 'MC_MCA_SUBACCOUNT';
  protected $collection_key = 'labelIds';
  
  public $accountType;
  
  public $automaticLabelIds;
  
  public $displayName;
  
  public $fullName;
  
  public $homepageUri;
  
  public $labelIds;
  
  public $name;
  
  public $parent;

  
  public function setAccountType($accountType)
  {
    $this->accountType = $accountType;
  }
  
  public function getAccountType()
  {
    return $this->accountType;
  }
  
  public function setAutomaticLabelIds($automaticLabelIds)
  {
    $this->automaticLabelIds = $automaticLabelIds;
  }
  
  public function getAutomaticLabelIds()
  {
    return $this->automaticLabelIds;
  }
  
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
  
  public function setHomepageUri($homepageUri)
  {
    $this->homepageUri = $homepageUri;
  }
  
  public function getHomepageUri()
  {
    return $this->homepageUri;
  }
  
  public function setLabelIds($labelIds)
  {
    $this->labelIds = $labelIds;
  }
  
  public function getLabelIds()
  {
    return $this->labelIds;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setParent($parent)
  {
    $this->parent = $parent;
  }
  
  public function getParent()
  {
    return $this->parent;
  }
}


class_alias(Account::class, 'Google_Service_Css_Account');
