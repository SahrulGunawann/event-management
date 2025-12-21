<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MemoryBankCustomizationConfigMemoryTopicManagedMemoryTopic extends \Google\Model
{
  
  public const MANAGED_TOPIC_ENUM_MANAGED_TOPIC_ENUM_UNSPECIFIED = 'MANAGED_TOPIC_ENUM_UNSPECIFIED';
  
  public const MANAGED_TOPIC_ENUM_USER_PERSONAL_INFO = 'USER_PERSONAL_INFO';
  
  public const MANAGED_TOPIC_ENUM_USER_PREFERENCES = 'USER_PREFERENCES';
  
  public const MANAGED_TOPIC_ENUM_KEY_CONVERSATION_DETAILS = 'KEY_CONVERSATION_DETAILS';
  
  public const MANAGED_TOPIC_ENUM_EXPLICIT_INSTRUCTIONS = 'EXPLICIT_INSTRUCTIONS';
  
  public $managedTopicEnum;

  
  public function setManagedTopicEnum($managedTopicEnum)
  {
    $this->managedTopicEnum = $managedTopicEnum;
  }
  
  public function getManagedTopicEnum()
  {
    return $this->managedTopicEnum;
  }
}


class_alias(GoogleCloudAiplatformV1MemoryBankCustomizationConfigMemoryTopicManagedMemoryTopic::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MemoryBankCustomizationConfigMemoryTopicManagedMemoryTopic');
