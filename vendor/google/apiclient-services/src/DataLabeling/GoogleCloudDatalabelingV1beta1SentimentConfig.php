<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1SentimentConfig extends \Google\Model
{
  
  public $enableLabelSentimentSelection;

  
  public function setEnableLabelSentimentSelection($enableLabelSentimentSelection)
  {
    $this->enableLabelSentimentSelection = $enableLabelSentimentSelection;
  }
  
  public function getEnableLabelSentimentSelection()
  {
    return $this->enableLabelSentimentSelection;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1SentimentConfig::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1SentimentConfig');
