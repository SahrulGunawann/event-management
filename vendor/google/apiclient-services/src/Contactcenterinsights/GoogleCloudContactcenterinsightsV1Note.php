<?php


namespace Google\Service\Contactcenterinsights;

class GoogleCloudContactcenterinsightsV1Note extends \Google\Model
{
  protected $assessmentNoteType = GoogleCloudContactcenterinsightsV1NoteAssessmentNote::class;
  protected $assessmentNoteDataType = '';
  
  public $content;
  protected $conversationTurnNoteType = GoogleCloudContactcenterinsightsV1NoteConversationTurnNote::class;
  protected $conversationTurnNoteDataType = '';
  
  public $createTime;
  
  public $name;
  protected $noteCreatorType = GoogleCloudContactcenterinsightsV1UserInfo::class;
  protected $noteCreatorDataType = '';
  protected $qaQuestionNoteType = GoogleCloudContactcenterinsightsV1NoteQaQuestionNote::class;
  protected $qaQuestionNoteDataType = '';
  
  public $updateTime;

  
  public function setAssessmentNote(GoogleCloudContactcenterinsightsV1NoteAssessmentNote $assessmentNote)
  {
    $this->assessmentNote = $assessmentNote;
  }
  
  public function getAssessmentNote()
  {
    return $this->assessmentNote;
  }
  
  public function setContent($content)
  {
    $this->content = $content;
  }
  
  public function getContent()
  {
    return $this->content;
  }
  
  public function setConversationTurnNote(GoogleCloudContactcenterinsightsV1NoteConversationTurnNote $conversationTurnNote)
  {
    $this->conversationTurnNote = $conversationTurnNote;
  }
  
  public function getConversationTurnNote()
  {
    return $this->conversationTurnNote;
  }
  
  public function setCreateTime($createTime)
  {
    $this->createTime = $createTime;
  }
  
  public function getCreateTime()
  {
    return $this->createTime;
  }
  
  public function setName($name)
  {
    $this->name = $name;
  }
  
  public function getName()
  {
    return $this->name;
  }
  
  public function setNoteCreator(GoogleCloudContactcenterinsightsV1UserInfo $noteCreator)
  {
    $this->noteCreator = $noteCreator;
  }
  
  public function getNoteCreator()
  {
    return $this->noteCreator;
  }
  
  public function setQaQuestionNote(GoogleCloudContactcenterinsightsV1NoteQaQuestionNote $qaQuestionNote)
  {
    $this->qaQuestionNote = $qaQuestionNote;
  }
  
  public function getQaQuestionNote()
  {
    return $this->qaQuestionNote;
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


class_alias(GoogleCloudContactcenterinsightsV1Note::class, 'Google_Service_Contactcenterinsights_GoogleCloudContactcenterinsightsV1Note');
