<?php


namespace Google\Service\DriveActivity;

class Comment extends \Google\Collection
{
  protected $collection_key = 'mentionedUsers';
  protected $assignmentType = Assignment::class;
  protected $assignmentDataType = '';
  protected $mentionedUsersType = User::class;
  protected $mentionedUsersDataType = 'array';
  protected $postType = Post::class;
  protected $postDataType = '';
  protected $suggestionType = Suggestion::class;
  protected $suggestionDataType = '';

  
  public function setAssignment(Assignment $assignment)
  {
    $this->assignment = $assignment;
  }
  
  public function getAssignment()
  {
    return $this->assignment;
  }
  
  public function setMentionedUsers($mentionedUsers)
  {
    $this->mentionedUsers = $mentionedUsers;
  }
  
  public function getMentionedUsers()
  {
    return $this->mentionedUsers;
  }
  
  public function setPost(Post $post)
  {
    $this->post = $post;
  }
  
  public function getPost()
  {
    return $this->post;
  }
  
  public function setSuggestion(Suggestion $suggestion)
  {
    $this->suggestion = $suggestion;
  }
  
  public function getSuggestion()
  {
    return $this->suggestion;
  }
}


class_alias(Comment::class, 'Google_Service_DriveActivity_Comment');
