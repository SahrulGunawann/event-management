<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SlackSource extends \Google\Collection
{
  protected $collection_key = 'channels';
  protected $channelsType = GoogleCloudAiplatformV1SlackSourceSlackChannels::class;
  protected $channelsDataType = 'array';

  
  public function setChannels($channels)
  {
    $this->channels = $channels;
  }
  
  public function getChannels()
  {
    return $this->channels;
  }
}


class_alias(GoogleCloudAiplatformV1SlackSource::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SlackSource');
