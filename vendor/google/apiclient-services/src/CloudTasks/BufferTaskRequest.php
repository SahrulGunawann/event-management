<?php


namespace Google\Service\CloudTasks;

class BufferTaskRequest extends \Google\Model
{
  protected $bodyType = HttpBody::class;
  protected $bodyDataType = '';

  
  public function setBody(HttpBody $body)
  {
    $this->body = $body;
  }
  
  public function getBody()
  {
    return $this->body;
  }
}


class_alias(BufferTaskRequest::class, 'Google_Service_CloudTasks_BufferTaskRequest');
