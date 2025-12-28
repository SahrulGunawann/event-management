<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowCxV3SubmitAnswerFeedbackRequest extends \Google\Model
{
  protected $answerFeedbackType = GoogleCloudDialogflowCxV3AnswerFeedback::class;
  protected $answerFeedbackDataType = '';
  
  public $responseId;
  
  public $updateMask;

  
  public function setAnswerFeedback(GoogleCloudDialogflowCxV3AnswerFeedback $answerFeedback)
  {
    $this->answerFeedback = $answerFeedback;
  }
  
  public function getAnswerFeedback()
  {
    return $this->answerFeedback;
  }
  
  public function setResponseId($responseId)
  {
    $this->responseId = $responseId;
  }
  
  public function getResponseId()
  {
    return $this->responseId;
  }
  
  public function setUpdateMask($updateMask)
  {
    $this->updateMask = $updateMask;
  }
  
  public function getUpdateMask()
  {
    return $this->updateMask;
  }
}


class_alias(GoogleCloudDialogflowCxV3SubmitAnswerFeedbackRequest::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowCxV3SubmitAnswerFeedbackRequest');
