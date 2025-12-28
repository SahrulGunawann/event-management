<?php


namespace Google\Service\DataLabeling;

class GoogleCloudDatalabelingV1beta1FeedbackMessage extends \Google\Model
{
  
  public $body;
  
  public $createTime;
  
  public $image;
  
  public $name;
  protected $operatorFeedbackMetadataType = GoogleCloudDatalabelingV1beta1OperatorFeedbackMetadata::class;
  protected $operatorFeedbackMetadataDataType = '';
  protected $requesterFeedbackMetadataType = GoogleCloudDatalabelingV1beta1RequesterFeedbackMetadata::class;
  protected $requesterFeedbackMetadataDataType = '';

  
  public function setBody($body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setImage($image)
  {
    $this->image = $image;
  }
  
  public function getImage()
  {
    return $this->image;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOperatorFeedbackMetadata(GoogleCloudDatalabelingV1beta1OperatorFeedbackMetadata $operatorFeedbackMetadata)
  {
    $this->operatorFeedbackMetadata = $operatorFeedbackMetadata;
  }
  
  public function getOperatorFeedbackMetadata()
  {
    return $this->operatorFeedbackMetadata;
  }
  
  public function setRequesterFeedbackMetadata(GoogleCloudDatalabelingV1beta1RequesterFeedbackMetadata $requesterFeedbackMetadata)
  {
    $this->requesterFeedbackMetadata = $requesterFeedbackMetadata;
  }
  
  public function getRequesterFeedbackMetadata()
  {
    return $this->requesterFeedbackMetadata;
  }
}


class_alias(GoogleCloudDatalabelingV1beta1FeedbackMessage::class, 'Google_Service_DataLabeling_GoogleCloudDatalabelingV1beta1FeedbackMessage');
