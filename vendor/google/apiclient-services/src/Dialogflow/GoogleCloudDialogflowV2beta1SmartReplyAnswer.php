<?php


namespace Google\Service\Dialogflow;

class GoogleCloudDialogflowV2beta1SmartReplyAnswer extends \Google\Model
{
  
  public $answerRecord;
  
  public $confidence;
  
  public $reply;

  
  public function setAnswerRecord($answerRecord)
  {
    $this->answerRecord = $answerRecord;
  }
  
  public function getAnswerRecord()
  {
    return $this->answerRecord;
  }
  
  public function setConfidence($confidence)
  {
    $this->confidence = $confidence;
  }
  
  public function getConfidence()
  {
    return $this->confidence;
  }
  
  public function setReply($reply)
  {
    $this->reply = $reply;
  }
  
  public function getReply()
  {
    return $this->reply;
  }
}


class_alias(GoogleCloudDialogflowV2beta1SmartReplyAnswer::class, 'Google_Service_Dialogflow_GoogleCloudDialogflowV2beta1SmartReplyAnswer');
