<?php


namespace Google\Service\DeveloperConnect;

class ProcessBitbucketDataCenterWebhookRequest extends \Google\Model
{
  protected $bodyType = HttpBody::class;
  protected $bodyDataType = '';

  
  public function setBody(HttpBody $body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
}


class_alias(ProcessBitbucketDataCenterWebhookRequest::class, 'Google_Service_DeveloperConnect_ProcessBitbucketDataCenterWebhookRequest');
