<?php


namespace Google\Service\CloudSearch;

class UpdateDraftActionMarkup extends \Google\Model
{
  protected $updateBccRecipientsType = UpdateBccRecipients::class;
  protected $updateBccRecipientsDataType = '';
  protected $updateBodyType = UpdateBody::class;
  protected $updateBodyDataType = '';
  protected $updateCcRecipientsType = UpdateCcRecipients::class;
  protected $updateCcRecipientsDataType = '';
  protected $updateSubjectType = UpdateSubject::class;
  protected $updateSubjectDataType = '';
  protected $updateToRecipientsType = UpdateToRecipients::class;
  protected $updateToRecipientsDataType = '';

  
  public function setUpdateBccRecipients(UpdateBccRecipients $updateBccRecipients)
  {
    $this->updateBccRecipients = $updateBccRecipients;
  }
  
  public function getUpdateBccRecipients()
  {
    return $this->updateBccRecipients;
  }
  
  public function setUpdateBody(UpdateBody $updateBody)
  {
    $this->updateBody = $updateBody;
  }
  
  public function getUpdateBody()
  {
    return $this->updateBody;
  }
  
  public function setUpdateCcRecipients(UpdateCcRecipients $updateCcRecipients)
  {
    $this->updateCcRecipients = $updateCcRecipients;
  }
  
  public function getUpdateCcRecipients()
  {
    return $this->updateCcRecipients;
  }
  
  public function setUpdateSubject(UpdateSubject $updateSubject)
  {
    $this->updateSubject = $updateSubject;
  }
  
  public function getUpdateSubject()
  {
    return $this->updateSubject;
  }
  
  public function setUpdateToRecipients(UpdateToRecipients $updateToRecipients)
  {
    $this->updateToRecipients = $updateToRecipients;
  }
  
  public function getUpdateToRecipients()
  {
    return $this->updateToRecipients;
  }
}


class_alias(UpdateDraftActionMarkup::class, 'Google_Service_CloudSearch_UpdateDraftActionMarkup');
