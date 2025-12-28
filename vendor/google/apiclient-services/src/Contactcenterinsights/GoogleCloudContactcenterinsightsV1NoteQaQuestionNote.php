<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1NoteQaQuestionNote extends \Google\Model
{
  
  public $qaQuestion;

  
  public function setQaQuestion($qaQuestion)
  {
    $this->qaQuestion = $qaQuestion;
  }
  
  public function getQaQuestion()
  {
    return $this->qaQuestion;
  }
}


class_alias(GoogleCloudContactcenterinsightsV1NoteQaQuestionNote::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1NoteQaQuestionNote');
