<?php


namespace Google\Service\Texttospeech\Resource;

use Google\Service\Texttospeech\SynthesizeSpeechRequest;
use Google\Service\Texttospeech\SynthesizeSpeechResponse;


class Text extends \Google\Service\Resource
{
  
  public function synthesize(SynthesizeSpeechRequest $postBody, $optParams = [])
  {
    $params = ['postBody' => $postBody];
    $params = array_merge($params, $optParams);
    return $this->call('synthesize', [$params], SynthesizeSpeechResponse::class);
  }
}


class_alias(Text::class, 'Google_Service_Texttospeech_Resource_Text');
