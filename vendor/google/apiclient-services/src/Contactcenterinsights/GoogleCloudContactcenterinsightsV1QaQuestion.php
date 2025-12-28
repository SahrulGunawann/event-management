<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1QaQuestion extends \Google\Collection
{
  
  public const QUESTION_TYPE_QA_QUESTION_TYPE_UNSPECIFIED = 'QA_QUESTION_TYPE_UNSPECIFIED';
  
  public const QUESTION_TYPE_CUSTOMIZABLE = 'CUSTOMIZABLE';
  
  public const QUESTION_TYPE_PREDEFINED = 'PREDEFINED';
  protected $collection_key = 'tags';
  
  public $abbreviation;
  protected $answerChoicesType = GoogleCloudContactcenterinsightsV1QaQuestionAnswerChoice::class;
  protected $answerChoicesDataType = 'array';
  
  public $answerInstructions;
  
  public $createTime;
  protected $metricsType = GoogleCloudContactcenterinsightsV1QaQuestionMetrics::class;
  protected $metricsDataType = '';
  
  public $name;
  
  public $order;
  protected $predefinedQuestionConfigType = GoogleCloudContactcenterinsightsV1QaQuestionPredefinedQuestionConfig::class;
  protected $predefinedQuestionConfigDataType = '';
  
  public $questionBody;
  
  public $questionType;
  
  public $tags;
  protected $tuningMetadataType = GoogleCloudContactcenterinsightsV1QaQuestionTuningMetadata::class;
  protected $tuningMetadataDataType = '';
  
  public $updateTime;

  
  public function setAbbreviation($abbreviation)
  {
    $this->abbreviation = $abbreviation;
  }
  
  public function getAbbreviation()
  {
    return $this->abbreviation;
  }
  
  public function setAnswerChoices($answerChoices)
  {
    $this->answerChoices = $answerChoices;
  }
  
  public function getAnswerChoices()
  {
    return $this->answerChoices;
  }
  
  public function setAnswerInstructions($answerInstructions)
  {
    $this->answerInstructions = $answerInstructions;
  }
  
  public function getAnswerInstructions()
  {
    return $this->answerInstructions;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setMetrics(GoogleCloudContactcenterinsightsV1QaQuestionMetrics $metrics)
  {
    $this->metrics = $metrics;
  }
  
  public function getMetrics()
  {
    return $this->metrics;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setOrder($order)
  {
    $this->order = $order;
  }
  
  public function getOrder()
  {
    return $this->order;
  }
  
  public function setPredefinedQuestionConfig(GoogleCloudContactcenterinsightsV1QaQuestionPredefinedQuestionConfig $predefinedQuestionConfig)
  {
    $this->predefinedQuestionConfig = $predefinedQuestionConfig;
  }
  
  public function getPredefinedQuestionConfig()
  {
    return $this->predefinedQuestionConfig;
  }
  
  public function setQuestionBody($questionBody)
  {
    $this->questionBody = $questionBody;
  }
  
  public function getQuestionBody()
  {
    return $this->questionBody;
  }
  
  public function setQuestionType($questionType)
  {
    $this->questionType = $questionType;
  }
  
  public function getQuestionType()
  {
    return $this->questionType;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
  
  public function setTuningMetadata(GoogleCloudContactcenterinsightsV1QaQuestionTuningMetadata $tuningMetadata)
  {
    $this->tuningMetadata = $tuningMetadata;
  }
  
  public function getTuningMetadata()
  {
    return $this->tuningMetadata;
  }
  
  public function setUpdateTime($updateTime)
  {
    $this->updateTime = $updateTime;
  }
  
  public function getUpdateTime()
  {
    return $this->updateTime;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1QaQuestion::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1QaQuestion');
