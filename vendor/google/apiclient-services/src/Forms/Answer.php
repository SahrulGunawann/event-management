<?php


namespace Google\Service\Forms;

class Answer extends \Google\Model
{
  protected $fileUploadAnswersType = FileUploadAnswers::class;
  protected $fileUploadAnswersDataType = '';
  protected $gradeType = Grade::class;
  protected $gradeDataType = '';
  
  public $questionId;
  protected $textAnswersType = TextAnswers::class;
  protected $textAnswersDataType = '';

  
  public function setFileUploadAnswers(FileUploadAnswers $fileUploadAnswers)
  {
    $this->fileUploadAnswers = $fileUploadAnswers;
  }
  
  public function getFileUploadAnswers()
  {
    return $this->fileUploadAnswers;
  }
  
  public function setGrade(Grade $grade)
  {
    $this->grade = $grade;
  }
  
  public function getGrade()
  {
    return $this->grade;
  }
  
  public function setQuestionId($questionId)
  {
    $this->questionId = $questionId;
  }
  
  public function getQuestionId()
  {
    return $this->questionId;
  }
  
  public function setTextAnswers(TextAnswers $textAnswers)
  {
    $this->textAnswers = $textAnswers;
  }
  
  public function getTextAnswers()
  {
    return $this->textAnswers;
  }
}


class_alias(Answer::class, 'Google_Service_Forms_Answer');
