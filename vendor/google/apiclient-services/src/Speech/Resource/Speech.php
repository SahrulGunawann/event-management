<?php


namespace Google\Service\Speech\Resource;

use Google\Service\Speech\LongRunningRecognizeRequest;
use Google\Service\Speech\Operation;
use Google\Service\Speech\RecognizeRequest;
use Google\Service\Speech\RecognizeResponse;


class Speech extends \Google\Service\Resource
{
  
  public function longrunningrecognize(LongRunningRecognizeRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('longrunningrecognize', [$params], Operation::class);
  }
  
  public function recognize(RecognizeRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('recognize', [$params], RecognizeResponse::class);
  }
}


class_alias(Speech::class, 'Google_Service_Speech_Resource_Speech');
