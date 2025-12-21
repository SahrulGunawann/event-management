<?php


namespace Google\Service\DisplayVideo;

class PublisherReviewStatus extends \Google\Model
{
  
  public $publisherName;
  
  public $status;

  
  public function setPublisherName($publisherName)
  {
    $this->publisherName = $publisherName;
  }
  
  public function getPublisherName()
  {
    return $this->publisherName;
  }
  
  public function setStatus($status)
  {
    $this->status = $status;
  }
  
  public function getStatus()
  {
    return $this->status;
  }
}


class_alias(PublisherReviewStatus::class, 'Google_Service_DisplayVideo_PublisherReviewStatus');
