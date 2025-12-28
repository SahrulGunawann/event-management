<?php


namespace Google\Service\Apigee;

class GoogleCloudApigeeV1SecurityReportResultMetadata extends \Google\Model
{
  
  public $expires;
  
  public $self;

  
  public function setExpires($expires)
  {
    $this->expires = $expires;
  }
  
  public function getExpires()
  {
    return $this->expires;
  }
  
  public function setSelf($self)
  {
    $this->self = $self;
  }
  
  public function getSelf()
  {
    return $this->self;
  }
}


class_alias(GoogleCloudApigeeV1SecurityReportResultMetadata::class, 'Google_Service_Apigee_GoogleCloudApigeeV1SecurityReportResultMetadata');
