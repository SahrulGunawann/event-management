<?php


namespace Google\Service\Forms;

class Question extends \Google\Model
{
  protected $choiceQuestionType = ChoiceQuestion::class;
  protected $choiceQuestionDataType = '';
  protected $dateQuestionType = DateQuestion::class;
  protected $dateQuestionDataType = '';
  protected $fileUploadQuestionType = FileUploadQuestion::class;
  protected $fileUploadQuestionDataType = '';
  protected $gradingType = Grading::class;
  protected $gradingDataType = '';
  
  public $questionId;
  protected $ratingQuestionType = RatingQuestion::class;
  protected $ratingQuestionDataType = '';
  
  public $required;
  protected $rowQuestionType = RowQuestion::class;
  protected $rowQuestionDataType = '';
  protected $scaleQuestionType = ScaleQuestion::class;
  protected $scaleQuestionDataType = '';
  protected $textQuestionType = TextQuestion::class;
  protected $textQuestionDataType = '';
  protected $timeQuestionType = TimeQuestion::class;
  protected $timeQuestionDataType = '';

  
  public function setChoiceQuestion(ChoiceQuestion $choiceQuestion)
  {
    $this->choiceQuestion = $choiceQuestion;
  }
  
  public function getChoiceQuestion()
  {
    return $this->choiceQuestion;
  }
  
  public function setDateQuestion(DateQuestion $dateQuestion)
  {
    $this->dateQuestion = $dateQuestion;
  }
  
  public function getDateQuestion()
  {
    return $this->dateQuestion;
  }
  
  public function setFileUploadQuestion(FileUploadQuestion $fileUploadQuestion)
  {
    $this->fileUploadQuestion = $fileUploadQuestion;
  }
  
  public function getFileUploadQuestion()
  {
    return $this->fileUploadQuestion;
  }
  
  public function setGrading(Grading $grading)
  {
    $this->grading = $grading;
  }
  
  public function getGrading()
  {
    return $this->grading;
  }
  
  public function setQuestionId($questionId)
  {
    $this->questionId = $questionId;
  }
  
  public function getQuestionId()
  {
    return $this->questionId;
  }
  
  public function setRatingQuestion(RatingQuestion $ratingQuestion)
  {
    $this->ratingQuestion = $ratingQuestion;
  }
  
  public function getRatingQuestion()
  {
    return $this->ratingQuestion;
  }
  
  public function setRequired($required)
  {
    $this->required = $required;
  }
  
  public function getRequired()
  {
    return $this->required;
  }
  
  public function setRowQuestion(RowQuestion $rowQuestion)
  {
    $this->rowQuestion = $rowQuestion;
  }
  
  public function getRowQuestion()
  {
    return $this->rowQuestion;
  }
  
  public function setScaleQuestion(ScaleQuestion $scaleQuestion)
  {
    $this->scaleQuestion = $scaleQuestion;
  }
  
  public function getScaleQuestion()
  {
    return $this->scaleQuestion;
  }
  
  public function setTextQuestion(TextQuestion $textQuestion)
  {
    $this->textQuestion = $textQuestion;
  }
  
  public function getTextQuestion()
  {
    return $this->textQuestion;
  }
  
  public function setTimeQuestion(TimeQuestion $timeQuestion)
  {
    $this->timeQuestion = $timeQuestion;
  }
  
  public function getTimeQuestion()
  {
    return $this->timeQuestion;
  }
}


class_alias(Question::class, 'Google_Service_Forms_Question');
