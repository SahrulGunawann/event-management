<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3DataStoreConnectionSignals extends \Google\Collection
{
  protected $collection_key = 'searchSnippets';
  
  public $answer;
  protected $answerGenerationModelCallSignalsType = GoogleCloudDialogflowCxV3DataStoreConnectionSignalsAnswerGenerationModelCallSignals::class;
  protected $answerGenerationModelCallSignalsDataType = '';
  protected $answerPartsType = GoogleCloudDialogflowCxV3DataStoreConnectionSignalsAnswerPart::class;
  protected $answerPartsDataType = 'array';
  protected $citedSnippetsType = GoogleCloudDialogflowCxV3DataStoreConnectionSignalsCitedSnippet::class;
  protected $citedSnippetsDataType = 'array';
  protected $groundingSignalsType = GoogleCloudDialogflowCxV3DataStoreConnectionSignalsGroundingSignals::class;
  protected $groundingSignalsDataType = '';
  protected $rewriterModelCallSignalsType = GoogleCloudDialogflowCxV3DataStoreConnectionSignalsRewriterModelCallSignals::class;
  protected $rewriterModelCallSignalsDataType = '';
  
  public $rewrittenQuery;
  protected $safetySignalsType = GoogleCloudDialogflowCxV3DataStoreConnectionSignalsSafetySignals::class;
  protected $safetySignalsDataType = '';
  protected $searchSnippetsType = GoogleCloudDialogflowCxV3DataStoreConnectionSignalsSearchSnippet::class;
  protected $searchSnippetsDataType = 'array';

  
  public function setAnswer($answer)
  {
    $this->answer = $answer;
  }
  
  public function getAnswer()
  {
    return $this->answer;
  }
  
  public function setAnswerGenerationModelCallSignals(GoogleCloudDialogflowCxV3DataStoreConnectionSignalsAnswerGenerationModelCallSignals $answerGenerationModelCallSignals)
  {
    $this->answerGenerationModelCallSignals = $answerGenerationModelCallSignals;
  }
  
  public function getAnswerGenerationModelCallSignals()
  {
    return $this->answerGenerationModelCallSignals;
  }
  
  public function setAnswerParts($answerParts)
  {
    $this->answerParts = $answerParts;
  }
  
  public function getAnswerParts()
  {
    return $this->answerParts;
  }
  
  public function setCitedSnippets($citedSnippets)
  {
    $this->citedSnippets = $citedSnippets;
  }
  
  public function getCitedSnippets()
  {
    return $this->citedSnippets;
  }
  
  public function setGroundingSignals(GoogleCloudDialogflowCxV3DataStoreConnectionSignalsGroundingSignals $groundingSignals)
  {
    $this->groundingSignals = $groundingSignals;
  }
  
  public function getGroundingSignals()
  {
    return $this->groundingSignals;
  }
  
  public function setRewriterModelCallSignals(GoogleCloudDialogflowCxV3DataStoreConnectionSignalsRewriterModelCallSignals $rewriterModelCallSignals)
  {
    $this->rewriterModelCallSignals = $rewriterModelCallSignals;
  }
  
  public function getRewriterModelCallSignals()
  {
    return $this->rewriterModelCallSignals;
  }
  
  public function setRewrittenQuery($rewrittenQuery)
  {
    $this->rewrittenQuery = $rewrittenQuery;
  }
  
  public function getRewrittenQuery()
  {
    return $this->rewrittenQuery;
  }
  
  public function setSafetySignals(GoogleCloudDialogflowCxV3DataStoreConnectionSignalsSafetySignals $safetySignals)
  {
    $this->safetySignals = $safetySignals;
  }
  
  public function getSafetySignals()
  {
    return $this->safetySignals;
  }
  
  public function setSearchSnippets($searchSnippets)
  {
    $this->searchSnippets = $searchSnippets;
  }
  
  public function getSearchSnippets()
  {
    return $this->searchSnippets;
  }
}


class_alias(GoogleCloudDialogflowCxV3DataStoreConnectionSignals::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3DataStoreConnectionSignals');
