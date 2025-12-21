<?php


namespace Google\Service\DiscoveryEngine;

class GoogleApiDistributionExemplar extends \Google\Collection
{
  protected $collection_key = 'attachments';
  
  public $attachments;
  
  public $timestamp;
  
  public $value;

  
  public function setAttachments($attachments)
  {
    $this->attachments = $attachments;
  }
  
  public function getAttachments()
  {
    return $this->attachments;
  }
  
  public function setTimestamp($timestamp)
  {
    $this->timestamp = $timestamp;
  }
  
  public function getTimestamp()
  {
    return $this->timestamp;
  }
  public function setValue($value)
  {
    $this->value = $value;
  }
  public function getValue()
  {
    return $this->value;
  }
}


class_alias(GoogleApiDistributionExemplar::class, 'Google_Service_DiscoveryEngine_GoogleApiDistributionExemplar');
