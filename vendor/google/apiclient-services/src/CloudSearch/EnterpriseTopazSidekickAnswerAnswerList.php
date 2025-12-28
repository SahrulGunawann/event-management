<?php


namespace Google\Service\CloudSearch;

class EnterpriseTopazSidekickAnswerAnswerList extends \Google\Collection
{
  public const TYPE_UNKNOWN = 'UNKNOWN';
  public const TYPE_PERSON_ADDRESS = 'PERSON_ADDRESS';
  public const TYPE_PERSON_BIRTHDAY = 'PERSON_BIRTHDAY';
  public const TYPE_PERSON_DEPARTMENT = 'PERSON_DEPARTMENT';
  public const TYPE_PERSON_DESK_LOCATION = 'PERSON_DESK_LOCATION';
  public const TYPE_PERSON_EMAIL = 'PERSON_EMAIL';
  public const TYPE_PERSON_JOB_TITLE = 'PERSON_JOB_TITLE';
  public const TYPE_PERSON_PHONE = 'PERSON_PHONE';
  protected $collection_key = 'labeledAnswer';
  protected $labeledAnswerType = EnterpriseTopazSidekickAnswerAnswerListLabeledAnswer::class;
  protected $labeledAnswerDataType = 'array';
  
  public $type;

  
  public function setLabeledAnswer($labeledAnswer)
  {
    $this->labeledAnswer = $labeledAnswer;
  }
  
  public function getLabeledAnswer()
  {
    return $this->labeledAnswer;
  }
  
  public function setType($type)
  {
    $this->type = $type;
  }
  
  public function getType()
  {
    return $this->type;
  }
}


class_alias(EnterpriseTopazSidekickAnswerAnswerList::class, 'Google_Service_CloudSearch_EnterpriseTopazSidekickAnswerAnswerList');
