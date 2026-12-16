<?php global $value, $pub_subaction; ?>
<?php
if (!defined('IN_SPYOGAME')) die("Hacking attempt");
?>

<div class="page_recherche">
    <form method="POST" action="index.php">
        <input type="hidden" name="action" value="<?php echo ACTION; ?>">
        <input type="hidden" name="subaction" value="<?php echo htmlentities($pub_subaction); ?>">

        <table class="og-table og-little-table">
            <thead>
                <tr>
                    <th colspan="3">Recherche secteur</th>
                </tr>
                <tr>
                    <th></th>
                    <th>Minimum</th>
                    <th>Maximum</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="tdstat">Galaxie</td>
                    <td class="tdvalue">
                        <input name="g_min" type="text" maxlength="2" size="3" value="<?php echo $value['g_min']; ?>">
                    </td>
                    <td class="tdvalue">
                        <input name="g_max" type="text" maxlength="2" size="3" value="<?php echo $value['g_max']; ?>">
                    </td>
                </tr>
                <tr>
                    <td class="tdstat">Système solaire</td>
                    <td class="tdvalue">
                        <input name="s_min" type="text" maxlength="3" size="3" value="<?php echo $value['s_min']; ?>">
                    </td>
                    <td class="tdvalue">
                        <input name="s_max" type="text" maxlength="3" size="3" value="<?php echo $value['s_max']; ?>">
                    </td>
                </tr>
                <tr>
                    <td class="tdstat">Non scanné depuis</td>
                    <td class="tdvalue">
                        <input name="since" type="text" maxlength="3" size="3" value="<?php echo $value['since']; ?>"> jour(s)
                    </td>
                    <td class="tdvalue"></td>
                </tr>
                <tr>
                    <td class="tdstat" colspan="3" style="text-align:center;">
                        <input class="og-button" type="submit" value="Chercher">
                    </td>
                </tr>
            </tbody>
        </table>
    </form>
</div>
