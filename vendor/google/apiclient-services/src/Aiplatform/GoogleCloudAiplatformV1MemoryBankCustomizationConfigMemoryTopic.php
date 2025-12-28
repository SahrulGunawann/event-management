<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1MemoryBankCustomizationConfigMemoryTopic extends \Google\Model
{
  protected $customMemoryTopicType = GoogleCloudAiplatformV1MemoryBankCustomizationConfigMemoryTopicCustomMemoryTopic::class;
  protected $customMemoryTopicDataType = '';
  protected $managedMemoryTopicType = GoogleCloudAiplatformV1MemoryBankCustomizationConfigMemoryTopicManagedMemoryTopic::class;
  protected $managedMemoryTopicDataType = '';

  
  public function setCustomMemoryTopic(GoogleCloudAiplatformV1MemoryBankCustomizationConfigMemoryTopicCustomMemoryTopic $customMemoryTopic)
  {
    $this->customMemoryTopic = $customMemoryTopic;
  }
  
  public function getCustomMemoryTopic()
  {
    return $this->customMemoryTopic;
  }
  
  public function setManagedMemoryTopic(GoogleCloudAiplatformV1MemoryBankCustomizationConfigMemoryTopicManagedMemoryTopic $managedMemoryTopic)
  {
    $this->managedMemoryTopic = $managedMemoryTopic;
  }
  
  public function getManagedMemoryTopic()
  {
    return $this->managedMemoryTopic;
  }
}


class_alias(GoogleCloudAiplatformV1MemoryBankCustomizationConfigMemoryTopic::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1MemoryBankCustomizationConfigMemoryTopic');
