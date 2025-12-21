<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MemoryTopicId extends \Google\Model
{
  
  public const MANAGED_MEMORY_TOPIC_MANAGED_TOPIC_ENUM_UNSPECIFIED = 'MANAGED_TOPIC_ENUM_UNSPECIFIED';
  
  public const MANAGED_MEMORY_TOPIC_USER_PERSONAL_INFO = 'USER_PERSONAL_INFO';
  
  public const MANAGED_MEMORY_TOPIC_USER_PREFERENCES = 'USER_PREFERENCES';
  
  public const MANAGED_MEMORY_TOPIC_KEY_CONVERSATION_DETAILS = 'KEY_CONVERSATION_DETAILS';
  
  public const MANAGED_MEMORY_TOPIC_EXPLICIT_INSTRUCTIONS = 'EXPLICIT_INSTRUCTIONS';
  
  public $customMemoryTopicLabel;
  
  public $managedMemoryTopic;

  
  public function setCustomMemoryTopicLabel($customMemoryTopicLabel)
  {
    $this->customMemoryTopicLabel = $customMemoryTopicLabel;
  }
  
  public function getCustomMemoryTopicLabel()
  {
    return $this->customMemoryTopicLabel;
  }
  
  public function setManagedMemoryTopic($managedMemoryTopic)
  {
    $this->managedMemoryTopic = $managedMemoryTopic;
  }
  
  public function getManagedMemoryTopic()
  {
    return $this->managedMemoryTopic;
  }
}


class_alias(GoogleCloudAiplatformV1MemoryTopicId::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MemoryTopicId');
