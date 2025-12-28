<?php


namespace Google\Service\Pubsub;

class ModifyPushConfigRequest extends \Google\Model
{
  protected $pushConfigType = PushConfig::class;
  protected $pushConfigDataType = '';

  
  public function setPushConfig(PushConfig $pushConfig)
  {
    $this->pushConfig = $pushConfig;
  }
  
  public function getPushConfig()
  {
    return $this->pushConfig;
  }
}


class_alias(ModifyPushConfigRequest::class, 'Google_Service_Pubsub_ModifyPushConfigRequest');
