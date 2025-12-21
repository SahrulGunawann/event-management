<?php


namespace Google\Service\CloudNaturalLanguage;

class XPSSpeechPreprocessStats extends \Google\Collection
{
  protected $collection_key = 'dataErrors';
  protected $dataErrorsType = XPSDataErrors::class;
  protected $dataErrorsDataType = 'array';
  
  public $numHumanLabeledExamples;
  
  public $numLogsExamples;
  
  public $numMachineTranscribedExamples;
  
  public $testExamplesCount;
  
  public $testSentencesCount;
  
  public $testWordsCount;
  
  public $trainExamplesCount;
  
  public $trainSentencesCount;
  
  public $trainWordsCount;

  
  public function setDataErrors($dataErrors)
  {
    $this->dataErrors = $dataErrors;
  }
  
  public function getDataErrors()
  {
    return $this->dataErrors;
  }
  
  public function setNumHumanLabeledExamples($numHumanLabeledExamples)
  {
    $this->numHumanLabeledExamples = $numHumanLabeledExamples;
  }
  
  public function getNumHumanLabeledExamples()
  {
    return $this->numHumanLabeledExamples;
  }
  
  public function setNumLogsExamples($numLogsExamples)
  {
    $this->numLogsExamples = $numLogsExamples;
  }
  
  public function getNumLogsExamples()
  {
    return $this->numLogsExamples;
  }
  
  public function setNumMachineTranscribedExamples($numMachineTranscribedExamples)
  {
    $this->numMachineTranscribedExamples = $numMachineTranscribedExamples;
  }
  
  public function getNumMachineTranscribedExamples()
  {
    return $this->numMachineTranscribedExamples;
  }
  
  public function setTestExamplesCount($testExamplesCount)
  {
    $this->testExamplesCount = $testExamplesCount;
  }
  
  public function getTestExamplesCount()
  {
    return $this->testExamplesCount;
  }
  
  public function setTestSentencesCount($testSentencesCount)
  {
    $this->testSentencesCount = $testSentencesCount;
  }
  
  public function getTestSentencesCount()
  {
    return $this->testSentencesCount;
  }
  
  public function setTestWordsCount($testWordsCount)
  {
    $this->testWordsCount = $testWordsCount;
  }
  
  public function getTestWordsCount()
  {
    return $this->testWordsCount;
  }
  
  public function setTrainExamplesCount($trainExamplesCount)
  {
    $this->trainExamplesCount = $trainExamplesCount;
  }
  
  public function getTrainExamplesCount()
  {
    return $this->trainExamplesCount;
  }
  
  public function setTrainSentencesCount($trainSentencesCount)
  {
    $this->trainSentencesCount = $trainSentencesCount;
  }
  
  public function getTrainSentencesCount()
  {
    return $this->trainSentencesCount;
  }
  
  public function setTrainWordsCount($trainWordsCount)
  {
    $this->trainWordsCount = $trainWordsCount;
  }
  
  public function getTrainWordsCount()
  {
    return $this->trainWordsCount;
  }
}


class_alias(XPSSpeechPreprocessStats::class, 'Google_Service_CloudNaturalLanguage_XPSSpeechPreprocessStats');
