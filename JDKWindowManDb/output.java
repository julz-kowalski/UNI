
import java.awt.BorderLayout;
import java.awt.Dimension;
import java.awt.event.ActionEvent;
import java.awt.event.ActionListener;

import javax.swing.JButton;
import javax.swing.JPanel;
import javax.swing.JScrollPane;
import javax.swing.JTable;


public class output extends JPanel implements ActionListener{

    static JButton btnmodify;
    static JButton btnrefresh;
    static JButton btnnext;
    static JButton btnback;

    static JTable entries;
    private int page = 1;

    public void relist(){
        // for each row
        try {
            for (int i = 0; i < 5; i++) {
                int dbIndex = (page * 5)-4 + i;
                System.out.println("index: "+dbIndex);
                    Course course = CourseInventory.getCourse(dbIndex);


                // cell population in row
                int ii = 0;
                System.out.println("course: "+course.toString());
                    entries.setValueAt(Integer.toString(dbIndex),i,ii); ii++;
                    entries.setValueAt(Integer.toString((course.getCode())), i, ii); ii++;
                    entries.setValueAt(course.getName(),i, ii); ii++;
                    entries.setValueAt(Integer.toString(course.getDuration()),i, ii); ii++;
                    entries.setValueAt(course.getInstructor(), i, ii);
        }
        } catch (Exception e) {
            System.err.println("failed to relist: "+e);
            page--; relist();
        }
    }

    public output(){
        btnmodify = new JButton("modify");
        btnrefresh = new JButton("refresh");
        btnnext = new JButton("next");
        btnback = new JButton("back");
        btnmodify.addActionListener(this);
        btnrefresh.addActionListener(this);
        btnnext.addActionListener(this);
        btnback.addActionListener(this);
        add(btnmodify, BorderLayout.NORTH);
        add(btnrefresh, BorderLayout.NORTH);
        add(btnnext, BorderLayout.NORTH);
        add(btnback, BorderLayout.NORTH);
        String[] Columns = {"Index","Code", "Name","Duration","Instructor"};
        String[][] data = new String[5][5];
        System.out.println("columns: "+Columns);
        entries = new JTable(data, Columns);
        // entries.setAutoResizeMode(JTable.AUTO_RESIZE_OFF);
        JScrollPane p = new JScrollPane(entries);
        p.setPreferredSize(new Dimension(400,300));
        entries.setFillsViewportHeight(true);
        add(p, BorderLayout.CENTER);
        // entries.setPreferredScrollableViewportSize(new Dimension(500, 200));
        // entries.setAutoResizeMode(JTable.AUTO_RESIZE_OFF);
        relist();
    }
   	@Override
	public void actionPerformed(ActionEvent e) {
		Object source = e.getSource();

		if(source == btnmodify){
		System.out.println("btnmodify pressed");
		CourseRegistrationSystem.setTab(1);
		}
		if(source == btnrefresh) {
		    System.out.println("btnrefresh pressed");
			relist();
		}
		if (source == btnnext) {
		    System.out.println("btnnext pressed");
			page++;
			relist();
		}
		if (source == btnback) {
            System.out.println("btnback pressed");
            if(page == 1){
                relist();
            } else{
                page--; relist();
		}

		}
	}
}
