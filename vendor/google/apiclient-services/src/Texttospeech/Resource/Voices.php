<?php


namespace Google\Service\Texttospeech\Resource;

use Google\Service\Texttospeech\ListVoicesResponse;


class Voices extends \Google\Service\Resource
{
  
  public function listVoices($optParams = [])
  {
    $params = [];
    $params = array_merge($params, $optParams);
    return $this->call('list', [$params], ListVoicesResponse::class);
  }
}


class_alias(Voices::class, 'Google_Service_Texttospeech_Resource_Voices');
