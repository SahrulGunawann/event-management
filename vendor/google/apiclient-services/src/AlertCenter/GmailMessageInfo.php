<?php


namespace Google\Service\AlertCenter;

class GmailMessageInfo extends \Google\Collection
{
  protected $collection_key = 'attachmentsSha256Hash';
  
  public $attachmentsSha256Hash;
  
  public $date;
  
  public $md5HashMessageBody;
  
  public $md5HashSubject;
  
  public $messageBodySnippet;
  
  public $messageId;
  
  public $recipient;
  
  public $sentTime;
  
  public $subjectText;

  
  public function setAttachmentsSha256Hash($attachmentsSha256Hash)
  {
    $this->attachmentsSha256Hash = $attachmentsSha256Hash;
  }
  
  public function getAttachmentsSha256Hash()
  {
    return $this->attachmentsSha256Hash;
  }
  
  public function setDate($date)
  {
    $this->date = $date;
  }
  
  public function getDate()
  {
    return $this->date;
  }
  
  public function setMd5HashMessageBody($md5HashMessageBody)
  {
    $this->md5HashMessageBody = $md5HashMessageBody;
  }
  
  public function getMd5HashMessageBody()
  {
    return $this->md5HashMessageBody;
  }
  
  public function setMd5HashSubject($md5HashSubject)
  {
    $this->md5HashSubject = $md5HashSubject;
  }
  
  public function getMd5HashSubject()
  {
    return $this->md5HashSubject;
  }
  
  public function setMessageBodySnippet($messageBodySnippet)
  {
    $this->messageBodySnippet = $messageBodySnippet;
  }
  
  public function getMessageBodySnippet()
  {
    return $this->messageBodySnippet;
  }
  
  public function setMessageId($messageId)
  {
    $this->messageId = $messageId;
  }
  
  public function getMessageId()
  {
    return $this->messageId;
  }
  
  public function setRecipient($recipient)
  {
    $this->recipient = $recipient;
  }
  
  public function getRecipient()
  {
    return $this->recipient;
  }
  
  public function setSentTime($sentTime)
  {
    $this->sentTime = $sentTime;
  }
  
  public function getSentTime()
  {
    return $this->sentTime;
  }
  
  public function setSubjectText($subjectText)
  {
    $this->subjectText = $subjectText;
  }
  
  public function getSubjectText()
  {
    return $this->subjectText;
  }
}


class_alias(GmailMessageInfo::class, 'Google_Service_AlertCenter_GmailMessageInfo');
