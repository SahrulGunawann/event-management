<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SpeculativeDecodingSpecNgramSpeculation extends \Google\Model
{
  
  public $ngramSize;

  
  public function setNgramSize($ngramSize)
  {
    $this->ngramSize = $ngramSize;
  }
  
  public function getNgramSize()
  {
    return $this->ngramSize;
  }
}


class_alias(GoogleCloudAiplatformV1SpeculativeDecodingSpecNgramSpeculation::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SpeculativeDecodingSpecNgramSpeculation');
