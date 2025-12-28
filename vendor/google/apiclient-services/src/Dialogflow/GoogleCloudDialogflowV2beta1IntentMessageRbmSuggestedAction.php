<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedAction extends \Google\Model
{
  protected $dialType = GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedActionRbmSuggestedActionDial::class;
  protected $dialDataType = '';
  protected $openUrlType = GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedActionRbmSuggestedActionOpenUri::class;
  protected $openUrlDataType = '';
  
  public $postbackData;
  protected $shareLocationType = GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedActionRbmSuggestedActionShareLocation::class;
  protected $shareLocationDataType = '';
  
  public $text;

  
  public function setDial(GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedActionRbmSuggestedActionDial $dial)
  {
    $this->dial = $dial;
  }
  
  public function getDial()
  {
    return $this->dial;
  }
  
  public function setOpenUrl(GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedActionRbmSuggestedActionOpenUri $openUrl)
  {
    $this->openUrl = $openUrl;
  }
  
  public function getOpenUrl()
  {
    return $this->openUrl;
  }
  
  public function setPostbackData($postbackData)
  {
    $this->postbackData = $postbackData;
  }
  
  public function getPostbackData()
  {
    return $this->postbackData;
  }
  
  public function setShareLocation(GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedActionRbmSuggestedActionShareLocation $shareLocation)
  {
    $this->shareLocation = $shareLocation;
  }
  
  public function getShareLocation()
  {
    return $this->shareLocation;
  }
  
  public function setText($text)
  {
    $this->text = $text;
  }
  
  public function getText()
  {
    return $this->text;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedAction::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageRbmSuggestedAction');
