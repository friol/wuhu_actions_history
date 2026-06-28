
Actions history plugin v0.1
<br/><br/>

<form method="GET" action="./pluginoptions.php?plugin=actions_history">
  <input type="hidden" name="plugin" value="actions_history">
  <label for="limit">Show latest:</label>
  <select name="limit" id="limit" onchange="this.form.submit();">
    <option value="5" <?php echo (isset($_GET['limit']) && $_GET['limit'] == 5) ? 'selected' : ''; ?>>5 actions</option>
    <option value="10" <?php echo (isset($_GET['limit']) && $_GET['limit'] == 10) ? 'selected' : ''; ?>>10 actions</option>
    <option value="20" <?php echo (isset($_GET['limit']) && $_GET['limit'] == 20) ? 'selected' : ''; ?>>20 actions</option>
  </select>
</form>

<br/>

<?php
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 5;

$query="SELECT 'user' as type,username as str,id as str2,' ' as fk3,regtime as tstamp,id from users UNION ".
"select 'entry' as type,title as str,userid as str2,compoid as fk3,uploadtime as tstamp,id " .
"from compoentries order by tstamp desc limit " . $limit;

$latestCompoentriesUploaded = SQLLib::selectRows($query);
?>

<table class="minuswiki">
  <tr >
    <th>Timestamp</th>
    <th style="width:70%">Event</th>
  </tr>

<?php
foreach($latestCompoentriesUploaded as $entry)
{
?>
  <tr>
    <td><?php echo $entry->tstamp; ?></td>
<?php    
    if ($entry->type=="entry")
    {
      //
      $username="Admin superuser";
      $userQuery="select username from users where id=".$entry->str2;
      $usrres = SQLLib::selectRows($userQuery);
      foreach($usrres as $usr)
      {
        $username=$usr->username;
      }

      //
      $componame="N/A";
      $compoQuery="select name from compos where id=".$entry->fk3;
      $compores = SQLLib::selectRows($compoQuery);
      foreach($compores as $cmp)
      {
        $componame=$cmp->name;
      }

      if ($username!="Admin superuser")
      {
        echo "<td> entry <a href=\"compos_entry_edit.php?id=". $entry->id ."\">".$entry->str . "</a> ".
        " uploaded by <a href=\"users.php?id=".$entry->str2."\">".$username."</a> in compo <a href=\"compos_entry_list.php?id=".$entry->fk3."\">".$componame."</a></td>";
      }
      else
      {
        echo "<td> entry <a href=\"compos_entry_edit.php?id=". $entry->id ."\">".$entry->str . "</a> ".
        " uploaded by Admin superuser in compo <a href=\"compos_entry_list.php?id=".$entry->fk3."\">".$componame."</a></td>";
      }
    }
    else if ($entry->type=="user")
    {
      $username="Admin superuser";
      $userQuery="select username from users where id=".$entry->str2;
      $usrres = SQLLib::selectRows($userQuery);
      foreach($usrres as $usr)
      {
        $username=$usr->username;
      }

      echo "<td> user <a href=\"users.php?id=".$entry->str2."\">".$username."</a> registered</td>";
    }
?>    
  </tr>

<?php
}
?>
</table>
