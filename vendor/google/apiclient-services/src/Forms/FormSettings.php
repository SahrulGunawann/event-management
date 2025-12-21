<?php


namespace Google\Service\Forms;

class FormSettings extends \Google\Model
{
  
  public const EMAIL_COLLECTION_TYPE_EMAIL_COLLECTION_TYPE_UNSPECIFIED = 'EMAIL_COLLECTION_TYPE_UNSPECIFIED';
  
  public const EMAIL_COLLECTION_TYPE_DO_NOT_COLLECT = 'DO_NOT_COLLECT';
  
  public const EMAIL_COLLECTION_TYPE_VERIFIED = 'VERIFIED';
  
  public const EMAIL_COLLECTION_TYPE_RESPONDER_INPUT = 'RESPONDER_INPUT';
  
  public $emailCollectionType;
  protected $quizSettingsType = QuizSettings::class;
  protected $quizSettingsDataType = '';

  
  public function setEmailCollectionType($emailCollectionType)
  {
    $this->emailCollectionType = $emailCollectionType;
  }
  
  public function getEmailCollectionType()
  {
    return $this->emailCollectionType;
  }
  
  public function setQuizSettings(QuizSettings $quizSettings)
  {
    $this->quizSettings = $quizSettings;
  }
  
  public function getQuizSettings()
  {
    return $this->quizSettings;
  }
}


class_alias(FormSettings::class, 'Google_Service_Forms_FormSettings');
