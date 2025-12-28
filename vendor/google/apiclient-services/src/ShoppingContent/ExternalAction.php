<?php


namespace Google\Service\ShoppingContent;

class ExternalAction extends \Google\Model
{
  
  public const TYPE_EXTERNAL_ACTION_TYPE_UNSPECIFIED = 'EXTERNAL_ACTION_TYPE_UNSPECIFIED';
  
  public const TYPE_REVIEW_PRODUCT_ISSUE_IN_MERCHANT_CENTER = 'REVIEW_PRODUCT_ISSUE_IN_MERCHANT_CENTER';
  
  public const TYPE_REVIEW_ACCOUNT_ISSUE_IN_MERCHANT_CENTER = 'REVIEW_ACCOUNT_ISSUE_IN_MERCHANT_CENTER';
  
  public const TYPE_LEGAL_APPEAL_IN_HELP_CENTER = 'LEGAL_APPEAL_IN_HELP_CENTER';
  
  public const TYPE_VERIFY_IDENTITY_IN_MERCHANT_CENTER = 'VERIFY_IDENTITY_IN_MERCHANT_CENTER';
  
  public $type;
  
  public $uri;

  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
  
  public function setUri($uri)
  {
    $this->uri = $uri;
  }
  
  public function getUri()
  {
    return $this->uri;
  }
}


class_alias(ExternalAction::class, 'Google_Service_ShoppingContent_ExternalAction');
