# Lessen van RAP

## De Atlas en zijn foutmeldingen

De Atlas is de editor in RAP waarin een gebruiker een Ampersand-script als populatie bewerkt.
Een typefout of een andere fout die de compiler signaleert, verschijnt in de Atlas als een overtreding van een procesregel, en een invariant houdt haar niet tegen.
Stef op 6 december 2026, nadat een sessie zulke fouten als invarianten had voorgesteld:
"De atlas bevat wel degelijk termen die niet kloppen, want anders kan hij geen foutmeldingen geven.
De gebruiker moet ook fouten kunnen maken en laten staan.
Dus de invarianten van FormalAmpersand, die overeenkomen met typefouten en andere fouten die de compiler signaleert, komen als procesregels in Ampersand.
De gebruiker kan ze dan oplossen als hij of zij de tijd rijp acht, maar kan intussen gewoon door-editen."
De uitzondering is de parser van termen.
Een term die als tekst in een veld staat, wordt in dezelfde transactie geparseerd, en een term met een parseerfout leidt tot een rollback.
Stef dezelfde avond: "Dit moet als transactie gebeuren, zodat de atlas alleen een correct geparseerde term kan opslaan.
Dat is dus wel een echte invariant: de parser mag geen fouten hebben of anders rollbacken."
