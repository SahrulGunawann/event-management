<?php


namespace Google\Service\Aiplatform;

class GoogleCloudAiplatformV1SpeculativeDecodingSpec extends \Google\Model
{
  protected $draftModelSpeculationType = GoogleCloudAiplatformV1SpeculativeDecodingSpecDraftModelSpeculation::class;
  protected $draftModelSpeculationDataType = '';
  protected $ngramSpeculationType = GoogleCloudAiplatformV1SpeculativeDecodingSpecNgramSpeculation::class;
  protected $ngramSpeculationDataType = '';
  
  public $speculativeTokenCount;

  
  public function setDraftModelSpeculation(GoogleCloudAiplatformV1SpeculativeDecodingSpecDraftModelSpeculation $draftModelSpeculation)
  {
    $this->draftModelSpeculation = $draftModelSpeculation;
  }
  
  public function getDraftModelSpeculation()
  {
    return $this->draftModelSpeculation;
  }
  
  public function setNgramSpeculation(GoogleCloudAiplatformV1SpeculativeDecodingSpecNgramSpeculation $ngramSpeculation)
  {
    $this->ngramSpeculation = $ngramSpeculation;
  }
  
  public function getNgramSpeculation()
  {
    return $this->ngramSpeculation;
  }
  
  public function setSpeculativeTokenCount($speculativeTokenCount)
  {
    $this->speculativeTokenCount = $speculativeTokenCount;
  }
  
  public function getSpeculativeTokenCount()
  {
    return $this->speculativeTokenCount;
  }
}


class_alias(GoogleCloudAiplatformV1SpeculativeDecodingSpec::class, 'Google_Service_Aiplatform_GoogleCloudAiplatformV1SpeculativeDecodingSpec');
