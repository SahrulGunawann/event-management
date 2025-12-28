<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1IntentMessageQuickReplies extends \Google\Collection
{
  protected $collection_key = 'quickReplies';
  
  public $quickReplies;
  
  public $title;

  
  public function setQuickReplies($quickReplies)
  {
    $this->quickReplies = $quickReplies;
  }
  
  public function getQuickReplies()
  {
    return $this->quickReplies;
  }
  
  public function setTitle($title)
  {
    $this->title = $title;
  }
  
  public function getTitle()
  {
    return $this->title;
  }
}


class_alias(GoogleCloudDialogflowV2beta1IntentMessageQuickReplies::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1IntentMessageQuickReplies');
