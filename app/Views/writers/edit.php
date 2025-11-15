<?php

echo <<<HTML
        <form method='post' action='/writers' enctype="multipart/form-data">
            <input type='hidden' name='_method' value='PATCH'>
            <input type="hidden" name="id" value="{$writer->id}">
            <fieldset>
                <table>
                    <tr>
                        <td><label for="name">Író</label></td>
                        <td><input type="text" name="name" id="name" value="{$writer->name}"></td>
                    </tr>
                    <tr>
                        <td><label for="bio">Bio</label></td>
                        <td><textarea type="text" name="bio" id="bio" class="bio">{$writer->bio}</textarea></td>
                    </tr>
                </table>
                <hr>
                <button type="submit" name="btn-update" class="btn-update">
                    <i class="fa fa-save"></i>&nbsp;Mentés
                </button>
                <a href="/writers">
                    <i class="fa fa-cancel"></i>&nbsp;Mégse
                </a>
            </fieldset>
        </form>
    HTML;