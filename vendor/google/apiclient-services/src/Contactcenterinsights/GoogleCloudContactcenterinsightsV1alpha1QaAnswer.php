<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1alpha1QaAnswer extends \Google\Collection
{
  protected $collection_key = 'tags';
  protected $answerSourcesType = GoogleCloudContactcenterinsightsV1alpha1QaAnswerAnswerSource::class;
  protected $answerSourcesDataType = 'array';
  protected $answerValueType = GoogleCloudContactcenterinsightsV1alpha1QaAnswerAnswerValue::class;
  protected $answerValueDataType = '';
  
  public $conversation;
  
  public $qaQuestion;
  
  public $questionBody;
  
  public $tags;

  
  public function setAnswerSources($answerSources)
  {
    $this->answerSources = $answerSources;
  }
  
  public function getAnswerSources()
  {
    return $this->answerSources;
  }
  
  public function setAnswerValue(GoogleCloudContactcenterinsightsV1alpha1QaAnswerAnswerValue $answerValue)
  {
    $this->answerValue = $answerValue;
  }
  
  public function getAnswerValue()
  {
    return $this->answerValue;
  }
  
  public function setConversation($conversation)
  {
    $this->conversation = $conversation;
  }
  
  public function getConversation()
  {
    return $this->conversation;
  }
  
  public function setQaQuestion($qaQuestion)
  {
    $this->qaQuestion = $qaQuestion;
  }
  
  public function getQaQuestion()
  {
    return $this->qaQuestion;
  }
  
  public function setQuestionBody($questionBody)
  {
    $this->questionBody = $questionBody;
  }
  
  public function getQuestionBody()
  {
    return $this->questionBody;
  }
  
  public function setTags($tags)
  {
    $this->tags = $tags;
  }
  
  public function getTags()
  {
    return $this->tags;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1alpha1QaAnswer::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1alpha1QaAnswer');
