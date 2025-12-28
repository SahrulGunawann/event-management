<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1FeedbackThread extends \Google\Model
{
  protected $feedbackThreadMetadataType = GoogleCloudDatalabelingV1beta1FeedbackThreadMetadata::class;
  protected $feedbackThreadMetadataDataType = '';
  
  public $name;

  
  public function setFeedbackThreadMetadata(GoogleCloudDatalabelingV1beta1FeedbackThreadMetadata $feedbackThreadMetadata)
  {
    $this->feedbackThreadMetadata = $feedbackThreadMetadata;
  }
  
  public function getFeedbackThreadMetadata()
  {
    return $this->feedbackThreadMetadata;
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


class_alias(GoogleCloudDatalabelingV1beta1FeedbackThread::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1FeedbackThread');
