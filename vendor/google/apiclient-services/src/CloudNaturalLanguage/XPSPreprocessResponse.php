<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSPreprocessResponse extends \Google\Model
{
  protected $outputExampleSetType = XPSExampleSet::class;
  protected $outputExampleSetDataType = '';
  protected $speechPreprocessRespType = XPSSpeechPreprocessResponse::class;
  protected $speechPreprocessRespDataType = '';
  protected $tablesPreprocessResponseType = XPSTablesPreprocessResponse::class;
  protected $tablesPreprocessResponseDataType = '';
  protected $translationPreprocessRespType = XPSTranslationPreprocessResponse::class;
  protected $translationPreprocessRespDataType = '';

  
  public function setOutputExampleSet(XPSExampleSet $outputExampleSet)
  {
    $this->outputExampleSet = $outputExampleSet;
  }
  
  public function getOutputExampleSet()
  {
    return $this->outputExampleSet;
  }
  
  public function setSpeechPreprocessResp(XPSSpeechPreprocessResponse $speechPreprocessResp)
  {
    $this->speechPreprocessResp = $speechPreprocessResp;
  }
  
  public function getSpeechPreprocessResp()
  {
    return $this->speechPreprocessResp;
  }
  
  public function setTablesPreprocessResponse(XPSTablesPreprocessResponse $tablesPreprocessResponse)
  {
    $this->tablesPreprocessResponse = $tablesPreprocessResponse;
  }
  
  public function getTablesPreprocessResponse()
  {
    return $this->tablesPreprocessResponse;
  }
  
  public function setTranslationPreprocessResp(XPSTranslationPreprocessResponse $translationPreprocessResp)
  {
    $this->translationPreprocessResp = $translationPreprocessResp;
  }
  
  public function getTranslationPreprocessResp()
  {
    return $this->translationPreprocessResp;
  }
}


class_alias(XPSPreprocessResponse::class, 'Google_Service_CloudNaturalLanguage_XPSPreprocessResponse');
