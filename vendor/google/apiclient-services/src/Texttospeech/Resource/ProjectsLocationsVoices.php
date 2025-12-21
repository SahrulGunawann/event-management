<?php


namespace Google\Service\Texttospeech\Resource;

use Google\Service\Texttospeech\Operation;
use Google\Service\Texttospeech\SynthesizeLongAudioRequest;


class ProjectsLocationsVoices extends \Google\Service\Resource
{
  
  public function synthesizeLongAudio($parent, SynthesizeLongAudioRequest $postBody, $optParams = [])
  {
    $params = ['parent' => $parent, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('synthesizeLongAudio', [$params], Operation::class);
  }
}


class_alias(ProjectsLocationsVoices::class, 'Google_Service_Texttospeech_Resource_ProjectsLocationsVoices');
