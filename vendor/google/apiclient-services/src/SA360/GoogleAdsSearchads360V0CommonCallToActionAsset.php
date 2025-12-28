<?php


namespace Google\Service\SA360;

class GoogleAdsSearchads360V0CommonCallToActionAsset extends \Google\Model
{
  
  public const CALL_TO_ACTION_UNSPECIFIED = 'UNSPECIFIED';
  
  public const CALL_TO_ACTION_UNKNOWN = 'UNKNOWN';
  
  public const CALL_TO_ACTION_LEARN_MORE = 'LEARN_MORE';
  
  public const CALL_TO_ACTION_GET_QUOTE = 'GET_QUOTE';
  
  public const CALL_TO_ACTION_APPLY_NOW = 'APPLY_NOW';
  
  public const CALL_TO_ACTION_SIGN_UP = 'SIGN_UP';
  
  public const CALL_TO_ACTION_CONTACT_US = 'CONTACT_US';
  
  public const CALL_TO_ACTION_SUBSCRIBE = 'SUBSCRIBE';
  
  public const CALL_TO_ACTION_DOWNLOAD = 'DOWNLOAD';
  
  public const CALL_TO_ACTION_BOOK_NOW = 'BOOK_NOW';
  
  public const CALL_TO_ACTION_SHOP_NOW = 'SHOP_NOW';
  
  public const CALL_TO_ACTION_BUY_NOW = 'BUY_NOW';
  
  public const CALL_TO_ACTION_DONATE_NOW = 'DONATE_NOW';
  
  public const CALL_TO_ACTION_ORDER_NOW = 'ORDER_NOW';
  
  public const CALL_TO_ACTION_PLAY_NOW = 'PLAY_NOW';
  
  public const CALL_TO_ACTION_SEE_MORE = 'SEE_MORE';
  
  public const CALL_TO_ACTION_START_NOW = 'START_NOW';
  
  public const CALL_TO_ACTION_VISIT_SITE = 'VISIT_SITE';
  
  public const CALL_TO_ACTION_WATCH_NOW = 'WATCH_NOW';
  
  public $callToAction;

  
  public function setCallToAction($callToAction)
  {
    $this->callToAction = $callToAction;
  }
  
  public function getCallToAction()
  {
    return $this->callToAction;
  }
}


class_alias(GoogleAdsSearchads360V0CommonCallToActionAsset::class, 'Google_Service_SA360_GoogleAdsSearchads360V0CommonCallToActionAsset');
