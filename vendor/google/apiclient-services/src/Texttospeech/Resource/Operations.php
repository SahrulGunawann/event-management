<?php


namespace Google\Service\Texttospeech\Resource;

use Google\Service\Texttospeech\CancelOperationRequest;
use Google\Service\Texttospeech\TexttospeechEmpty;


class Operations extends \Google\Service\Resource
{
  
  public function cancel($name, CancelOperationRequest $postBody, $optParams = [])
  {
    $params = ['name' => $name, 'postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('cancel', [$params], TexttospeechEmpty::class);
  }
  
  public function delete($name, $optParams = [])
  {
    $params = ['name' => $name];
    $params = array_merge($params, $optParams);
    return $this->call('delete', [$params], TexttospeechEmpty::class);
  }
}


class_alias(Operations::class, 'Google_Service_Texttospeech_Resource_Operations');
