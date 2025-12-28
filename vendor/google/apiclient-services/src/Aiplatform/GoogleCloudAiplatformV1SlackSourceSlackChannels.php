<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SlackSourceSlackChannels extends \Google\Collection
{
  protected $collection_key = 'channels';
  protected $apiKeyConfigType = GoogleCloudAiplatformV1ApiAuthApiKeyConfig::class;
  protected $apiKeyConfigDataType = '';
  protected $channelsType = GoogleCloudAiplatformV1SlackSourceSlackChannelsSlackChannel::class;
  protected $channelsDataType = 'array';

  
  public function setApiKeyConfig(GoogleCloudAiplatformV1ApiAuthApiKeyConfig $apiKeyConfig)
  {
    $this->apiKeyConfig = $apiKeyConfig;
  }
  
  public function getApiKeyConfig()
  {
    return $this->apiKeyConfig;
  }
  
  public function setChannels($channels)
  {
    $this->channels = $channels;
  }
  
  public function getChannels()
  {
    return $this->channels;
  }
}


class_alias(GoogleCloudAiplatformV1SlackSourceSlackChannels::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SlackSourceSlackChannels');
