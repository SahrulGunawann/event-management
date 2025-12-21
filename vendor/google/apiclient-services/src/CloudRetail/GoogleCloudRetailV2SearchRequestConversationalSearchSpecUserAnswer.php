<?php


namespace Google\Service\CloudRetail;

class GoogleCloudRetailV2SearchRequestConversationalSearchSpecUserAnswer extends \Google\Model
{
  protected $selectedAnswerType = GoogleCloudRetailV2SearchRequestConversationalSearchSpecUserAnswerSelectedAnswer::class;
  protected $selectedAnswerDataType = '';
  
  public $textAnswer;

  
  public function setSelectedAnswer(GoogleCloudRetailV2SearchRequestConversationalSearchSpecUserAnswerSelectedAnswer $selectedAnswer)
  {
    $this->selectedAnswer = $selectedAnswer;
  }
  
  public function getSelectedAnswer()
  {
    return $this->selectedAnswer;
  }
  
  public function setTextAnswer($textAnswer)
  {
    $this->textAnswer = $textAnswer;
  }
  
  public function getTextAnswer()
  {
    return $this->textAnswer;
  }
}


class_alias(GoogleCloudRetailV2SearchRequestConversationalSearchSpecUserAnswer::class, 'Google_Service_CloudRetail_GoogleCloudRetailV2SearchRequestConversationalSearchSpecUserAnswer');
