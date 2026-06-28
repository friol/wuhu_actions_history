<?php
/*
Plugin name: Actions history
Description: Shows recent actions (uploads, votes, anything) 
*/
function actionshistory_addmenu( $data )
{
  $data["links"]["pluginoptions.php?plugin=actions_history"] = "Actions history";
}

add_hook("admin_menu","actionshistory_addmenu");
?>
