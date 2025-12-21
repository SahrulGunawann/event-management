<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageBrowseCarouselCardBrowseCarouselCardItemOpenUrlAction extends \Google\Model
{
  
  public const URL_TYPE_HINT_URL_TYPE_HINT_UNSPECIFIED = 'URL_TYPE_HINT_UNSPECIFIED';
  
  public const URL_TYPE_HINT_AMP_ACTION = 'AMP_ACTION';
  
  public const URL_TYPE_HINT_AMP_CONTENT = 'AMP_CONTENT';
  
  public $url;
  
  public $urlTypeHint;

  
  public function setUrl($url)
  {
    $this->url = $url;
  }
  
  public function getUrl()
  {
    return $this->url;
  }
  
  public function setUrlTypeHint($urlTypeHint)
  {
    $this->urlTypeHint = $urlTypeHint;
  }
  
  public function getUrlTypeHint()
  {
    return $this->urlTypeHint;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageBrowseCarouselCardBrowseCarouselCardItemOpenUrlAction::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageBrowseCarouselCardBrowseCarouselCardItemOpenUrlAction');
